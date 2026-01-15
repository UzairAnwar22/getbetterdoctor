<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Medication;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class MedicationExport implements FromCollection, WithHeadings
{
  /**
	* @return \Illuminate\Support\Collection
	*/
	public function collection(): Collection {
		$medications = Medication::with('treatment')
			->orderBy('id', 'desc')
			->get();

		return $medications->map(function ($medication) {
			return [
				'id' => $medication->id,
				'treatment' => $medication->treatment->name,
				'mdi_intake_id' => $medication->md_ques_id,
				'name' => $medication->name,
				'slug' => $medication->slug,
				'image' => $medication->image,
				'banner_image' => $medication->banner_image,
				'short_description' => $medication->short_desc,
				'description' => $medication->description,
				'generic_name' => $medication->generic_name,
				'generic_form' => $medication->generic_form,
				'title' => $medication->title,
				'short_info' => $medication->short_description,
				'stats' => $medication->stats,
				'full_description' => $medication->full_description,
				'drug_safety_facts' => $medication->drug_safety_info,
				'faqs' => json_decode($medication->faqs, true),
				'sort' => $medication->sort,
				'is_active' => $medication->status ? 'Yes' : 'No',
				'created_at' => $medication->created_at,
				'updated_at' => $medication->updated_at 
			];
		});
	}

	public function headings(): array {
		return [
			'ID', 
			'Treatment',
			'MDI Intake ID', 
			'Name', 
			'Slug', 
			'Image', 
			'Banner Image',
			'Short Description',
			'Description',
			'Generic Name',
			'Generic Form',
			'Title',
			'Short Info',
			'Stats',
			'Full Description',
			'Drug Safety Facts',
			'FAQs',
			'Sort',
			'Is Active?',
			'Created At',
			'Updated At'
		];
	}
}