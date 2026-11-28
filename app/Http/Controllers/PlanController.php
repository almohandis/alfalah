<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Juz;
use App\Models\Part;
use App\Models\ReviewPlan;
use App\Models\SavePlan;
use App\Services\PlanParts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function __construct(private PlanParts $planParts)
    {
    }

    // Folders
    public function folders()
    {
        $folders = Folder::get();
        return view('folders', [
            'folders'   => $folders,
        ]);
    }
    public function foldersSavePlans()
    {
        // whereHas('savePlans')->
        $folders = Folder::where('type', 0)->get();

        return view('folders-save-plans', [
            'folders'   => $folders,
        ]);
    }
    public function foldersReviewPlans()
    {
        // whereHas('reviewPlans')->
        $folders = Folder::where('type', 1)->get();

        return view('folders-review-plans', [
            'folders'   => $folders,
        ]);
    }

    public function addFolder()
    {
        return view('add-folder');
    }
    public function createFolder(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'type'  => 'required',
        ]);
        Folder::create([
            'name'  => $request->name,
            'type'  => $request->type,
        ]);
        return redirect()->back()->withSuccess('تم إضافة المجلد بنجاح');
    }
    public function editFolder(Folder $folder)
    {
        return view('edit-folder', [
            'folder'    => $folder,
        ]);
    }
    public function updateFolder(Request $request, Folder $folder)
    {
        $request->validate([
            'name'  => 'required',
            'type'  => 'required',
        ]);
        if ($folder->type == 0 && $request->type == 1 && $folder->savePlans->count() > 0) {
            return redirect()->back()->withErrors('لا يمكن تحويل المجلد من حفظ إلى مراجعة لأن هذا المجلد يحتوي على خطط حفظ');
        } else if ($folder->type == 1 && $request->type == 0 && $folder->reviewPlans->count() > 0) {
            return redirect()->back()->withErrors('لا يمكن تحويل المجلد من مراجعة إلى حفظ لأن هذا المجلد يحتوي على خطط مراجعة');
        }
        $folder->update([
            'name'  => $request->name,
            'type'  => $request->type,
        ]);
        return redirect()->back()->withSuccess('تم تعديل المجلد بنجاح');
    }
    public function deleteFolder(Folder $folder)
    {
        if ($folder->savePlans->count() == 0 && $folder->reviewPlans->count() == 0) {
            $folder->delete();
            return redirect()->back()->withSuccess('تم حذف المجلد بنجاح');
        }
        return redirect()->back()->withErrors('لا يمكن حذف المجلد لأنه مرتبط بخطط');
    }

    // Save plans
    public function savePlans($folder_id)
    {
        $plans = SavePlan::with('juzs')->where('folder_id', $folder_id)->get();
        $plans->folder = Folder::find($folder_id)->name;
        return view('save-plans', [
            'plans' =>  $plans,
        ]);
    }
    public function addSavePlan()
    {
        // get folders to select from
        $folders = Folder::where('type', 0)->get();
        return view('add-save-plan', [
            'folders'   => $folders,
        ]);
    }
    public function createSavePlan(Request $request)
    {
        $data = $this->validateSavePlan($request);
        if ($data instanceof RedirectResponse) {
            return $data;
        }
        $plan = SavePlan::create($data['attributes']);
        $plan->juzs()->sync($data['juzs']);
        return redirect()->back()->withSuccess('تم إضافة الخطة بنجاح');
    }
    public function printSavePlan(SavePlan $plan)
    {
        $parts = $this->planParts->savePlanParts($plan);

        /**
         * Calculate variables for the table
         */
        $number_of_parts = $parts->count();
        $number_of_actual_parts = ceil($number_of_parts / ($plan->save_faces * 2));
        $number_of_days = $plan->is_same ? $number_of_actual_parts * $plan->days : $number_of_actual_parts;
        $number_of_weeks = $plan->is_same ? $number_of_actual_parts : ceil($number_of_actual_parts / $plan->days);

        return view('print-save-plan', [
            'parts' => $parts,
            'plan' => $plan,
            'num_parts' =>  $number_of_parts,
            'num_actual_parts'  => $number_of_actual_parts,
            'num_days'  => $number_of_days,
            'num_weeks' => $number_of_weeks,
        ]);
    }
    public function editSavePlan(SavePlan $plan)
    {
        $folders = Folder::where('type', 0)->get();
        return view('edit-save-plan', [
            'plan' => $plan,
            'folders'   => $folders,
        ]);
    }
    public function updateSavePlan(Request $request, SavePlan $plan)
    {
        $data = $this->validateSavePlan($request);
        if ($data instanceof RedirectResponse) {
            return $data;
        }
        $plan->update($data['attributes']);
        $plan->juzs()->sync($data['juzs']);
        return redirect()->back()->withSuccess('تم تعديل الخطة بنجاح');
    }
    public function deleteSavePlan(SavePlan $plan)
    {
        $plan->delete();
        return redirect()->back()->withSuccess('تم حذف الخطة بنجاح');
    }

    /**
     * Validate a save plan request.
     * Returns ['attributes' => [...], 'juzs' => [...]] or a redirect back with errors and input.
     */
    private function validateSavePlan(Request $request): array|RedirectResponse
    {
        $request->validate([
            'name' => 'required',
            'folder_id' => 'required',
            'juz_text'  =>  'required',
            'day_text'  =>  'required',
            'face_text' =>  'required',
            'direction' => 'required|in:0,1',
            'juzs' => 'required|array|min:1',
            'juzs.*' => 'integer|between:1,30|distinct',
            'save_faces' => 'required',
            'days'  => 'required',
        ], [
            'juzs.required' => 'اختر جزءًا واحدًا على الأقل',
            'juzs.min' => 'اختر جزءًا واحدًا على الأقل',
        ]);
        if ($request->confirm_faces) {
            if ($request->confirm_faces < $request->save_faces) {
                return redirect()->back()->withErrors('أوجه التثبيت يجب أن تكون أكبر من أو تساوي أوجه الحفظ')->withInput();
            }
        }

        $juzs = array_values(array_map('intval', $request->juzs));
        $direction = (bool) $request->direction;

        if (!$direction && $this->planParts->incompleteSurahsForReverse($juzs)) {
            return redirect()->back()
                ->withErrors('لا يمكن إنشاء خطة بالاتجاه من الناس إلى الفاتحة لأن الأجزاء المختارة لا تحتوي على سور كاملة')
                ->withInput();
        }

        return [
            'attributes' => [
                'name'  => $request->name,
                'folder_id' => $request->folder_id,
                'juz_text'  => $request->juz_text,
                'day_text'  => $request->day_text,
                'face_text' => $request->face_text,
                'direction' => $request->direction,
                'juz'   => $this->planParts->firstJuzInPlanOrder($juzs, $direction),
                'save_faces'    => $request->save_faces,
                'confirm_faces' => $request->confirm_faces ?? 0,
                'days'  => $request->days,
                'is_same'   => $request->is_same ?? 0,
            ],
            'juzs' => $juzs,
        ];
    }

    // Review plans
    public function reviewPlans($folder_id)
    {
        $plans = ReviewPlan::where('folder_id', $folder_id)->get();
        $plans->folder = Folder::find($folder_id)->name;
        // return $plans[1]->juzs[0]->id;
        return view('review-plans', [
            'plans' =>  $plans,
        ]);
    }
    public function addReviewPlan()
    {
        $folders = Folder::where('type', 1)->get();
        $juzs = Juz::get();
        return view('add-review-plan', [
            'juzs'  => $juzs,
            'folders'   => $folders,
        ]);
    }
    public function createReviewPlan(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'folder_id' => 'required', // 'folder_id' => 'required|exists:folders,id
            'juz_text'  =>  'required',
            'day_text'  =>  'required',
            'face_text' =>  'required',
            'review_faces' => 'required',
            'days'  => 'required',
            'juzs'  => 'required',
        ]);
        $plan = ReviewPlan::create([
            'name'  => $request->name,
            'folder_id' => $request->folder_id,
            'juz_text'  => $request->juz_text,
            'day_text'  => $request->day_text,
            'face_text' => $request->face_text,
            'review_faces'    => $request->review_faces,
            'days'  => $request->days,
        ]);

        foreach ($request->juzs as $juz) {
            $plan->juzs()->attach($juz);
        }

        return redirect()->back()->withSuccess('تم إضافة الخطة بنجاح');
    }
    public function printReviewPlan(ReviewPlan $plan)
    {
        $juzs = $plan->juzs->pluck('id');
        $parts = Part::whereIn('juz', $juzs)->get();

        $number_of_parts = $parts->count();
        $number_of_actual_parts = ceil($number_of_parts / ($plan->review_faces * 2));
        $number_of_days = $number_of_actual_parts;
        $number_of_weeks = ceil($number_of_actual_parts / $plan->days);

        return view('print-review-plan', [
            'parts' => $parts,
            'plan' => $plan,
            'num_parts' =>  $number_of_parts,
            'num_actual_parts'  => $number_of_actual_parts,
            'num_days'  => $number_of_days,
            'num_weeks' => $number_of_weeks,
        ]);
    }
    public function editReviewPlan(ReviewPlan $plan)
    {
        $folders = Folder::where('type', 1)->get();
        $juzs = Juz::get();
        return view('edit-review-plan', [
            'plan'  => $plan,
            'juzs'  => $juzs,
            'folders'   => $folders,
        ]);
    }
    public function updateReviewPlan(Request $request, ReviewPlan $plan)
    {
        $request->validate([
            'name' => 'required',
            'folder_id' => 'required', // 'folder_id' => 'required|exists:folders,id
            'juz_text'  =>  'required',
            'day_text'  =>  'required',
            'face_text' =>  'required',
            'review_faces' => 'required',
            'days'  => 'required',
            'juzs'  => 'required',
        ]);
        $plan->update([
            'name'  => $request->name,
            'folder_id' => $request->folder_id,
            'juz_text'  => $request->juz_text,
            'day_text'  => $request->day_text,
            'face_text' => $request->face_text,
            'review_faces'    => $request->review_faces,
            'days'  => $request->days,
        ]);

        $plan->juzs()->detach();

        foreach ($request->juzs as $juz) {
            $plan->juzs()->attach($juz);
        }

        return redirect()->back()->withSuccess('تم تعديل الخطة بنجاح');
    }
    public function deleteReviewPlan(ReviewPlan $plan)
    {
        $plan->delete();
        return redirect()->back()->withSuccess('تم حذف الخطة بنجاح');
    }
}
