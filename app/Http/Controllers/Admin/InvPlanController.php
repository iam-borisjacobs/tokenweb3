<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Plans;
use App\Models\User_plans;

use Illuminate\Support\Facades\Storage;

class InvPlanController extends Controller
{
    /**
     * Shared default plan asset filenames that must never be deleted from disk when removing/replacing a plan image.
     */
    protected const PROTECTED_DEFAULT_IMAGES = [
        'plan_bronze_ecx.jpg',
        'plan_silver_ecx.jpg',
        'plan_gold_ecx.jpg',
        'plan_diamond_ecx.jpg',
        'plan_bronze_badge.jpg',
        'plan_silver_badge.jpg',
        'plan_gold_badge.jpg',
        'plan_diamond_badge.jpg',
        'truck_logistics_fleet.jpg',
        'truck_peterbilt_freight.jpg',
        'truck_freightliner_cascadia.jpg',
        'truck_volvo_bridge.jpg',
    ];

    /**
     * Mirror a stored plan image across public & root theme asset folders for reliable serving.
     */
    protected function mirrorPlanImage(string $storedPath): void
    {
        $sourcePath = Storage::disk('public')->path($storedPath);
        if (!is_file($sourcePath)) {
            return;
        }

        $baseName = basename($storedPath);
        $targets = [
            public_path('photos'),
            public_path('themes/ecx/assets/images/plans'),
            base_path('themes/ecx/assets/images/plans'),
        ];

        foreach ($targets as $dir) {
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            if (is_dir($dir)) {
                @copy($sourcePath, $dir . DIRECTORY_SEPARATOR . $baseName);
            }
        }
    }

    /**
     * Delete a custom plan image from storage and mirrors without deleting shared default assets.
     */
    protected function deleteCustomPlanImage(?string $imagePath): void
    {
        if (empty($imagePath)) {
            return;
        }

        $base = basename($imagePath);
        if (in_array($base, self::PROTECTED_DEFAULT_IMAGES, true)) {
            return;
        }

        Storage::disk('public')->delete($imagePath);
        @unlink(public_path('photos/' . $base));
        @unlink(public_path('themes/ecx/assets/images/plans/' . $base));
        @unlink(base_path('themes/ecx/assets/images/plans/' . $base));
    }

    // Add plan request
    public function addplan(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'min_price' => 'required',
            'max_price' => 'required',
            'minr' => 'required',
            'maxr' => 'required',
            'expiration' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        $plan = new Plans();
        $plan->name = $request['name'];
        $plan->price = $request['price'];
        $plan->min_price = $request['min_price'];
        $plan->max_price = $request['max_price'];
        $plan->minr = $request['minr'];
        $plan->maxr = $request['maxr'];
        $plan->gift = $request['gift'] ?? 0;
        $plan->expected_return = $request->input('return');
        $plan->increment_type = $request['t_type'];
        $plan->increment_interval = $request['t_interval'];
        $plan->increment_amount = $request['t_amount'];
        $plan->expiration = $request['expiration'];
        $plan->type = 'Main';
        $plan->category = $request->input('category', 'crypto');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $storedPath = $file->store('photos', 'public');
                $plan->image = $storedPath;
                $this->mirrorPlanImage($storedPath);
            }
        }

        $plan->save();
        return redirect()->route('plans')->with('success', 'Plan created successfully!');
    }

    // Update plan
    public function updateplan(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'name' => 'required',
            'price' => 'required',
            'min_price' => 'required',
            'max_price' => 'required',
            'minr' => 'required',
            'maxr' => 'required',
            'expiration' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
        ]);

        $plan = Plans::findOrFail($request['id']);

        // Handle image removal if requested
        if (!empty($request['remove_image']) && $request['remove_image'] == '1') {
            $this->deleteCustomPlanImage($plan->image);
            $plan->image = null;
        }

        // Handle new image upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $this->deleteCustomPlanImage($plan->image);
                $storedPath = $file->store('photos', 'public');
                $plan->image = $storedPath;
                $this->mirrorPlanImage($storedPath);
            }
        }

        $plan->name = $request['name'];
        $plan->price = $request['price'];
        $plan->min_price = $request['min_price'];
        $plan->max_price = $request['max_price'];
        $plan->minr = $request['minr'];
        $plan->maxr = $request['maxr'];
        $plan->gift = $request['gift'] ?? 0;
        if ($request->has('return')) {
            $plan->expected_return = $request['return'];
        }
        $plan->increment_type = $request['t_type'];
        $plan->increment_amount = $request['t_amount'];
        $plan->increment_interval = $request['t_interval'];
        $plan->expiration = $request['expiration'];
        $plan->category = $request->input('category', $plan->category ?? 'crypto');
        // Normalize non-Promo plans to 'Main' so category conversions always reflect across admin & frontend
        if (strtolower((string) $plan->type) !== 'promo') {
            $plan->type = 'Main';
        }
        $plan->save();

        return redirect()->back()->with('success', 'Plan Successfully Updated');
    }

    // Trash Plans route
    public function trashplan($id)
    {
        $plan = Plans::find($id);
        if ($plan && !empty($plan->image)) {
            $this->deleteCustomPlanImage($plan->image);
        }

        // Delete this plan from every user account that has bought this plan
        $usersplan = User_plans::where('plan', $id)->get();
        if (count($usersplan) > 0) {
            foreach ($usersplan as $plns) {
                User_plans::where('id', $plns->id)->delete();
            }
        }

        // Remove users from the plan before deleting
        $users = User::where('plan', $id)->get();
        foreach ($users as $user) {
            User::where('id', $user->id)->update([
                'plan' => 0,
            ]);
        }

        if ($plan) {
            $plan->delete();
        }

        return redirect()->back()->with('success', 'Investment Plan deleted Successfully!');
    }
}
