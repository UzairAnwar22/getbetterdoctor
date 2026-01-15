<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Treatment;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class TreatmentExport implements FromCollection, WithHeadings
{
  /**
	* @return \Illuminate\Support\Collection
	*/
	public function collection(): Collection {
		$treatments = Treatment::orderBy('id', 'desc')
			->get();

		return $treatments->map(function ($treatment) {
			return [
				'id' => $treatment->id,
				'name' => $treatment->name,
				'slug' => $treatment->slug,
				'title' => $treatment->title,
				'image' => $treatment->image,
				'description' => $treatment->description,
				'is_show_menu' => $treatment->is_show_menu ? 'Yes' : 'No',
				'is_active' => $treatment->status ? 'Yes' : 'No',
				'created_at' => $treatment->created_at,
				'updated_at' => $treatment->updated_at 
			];
		});
	}

	public function headings(): array {
		return [
			'ID', 
			'Name', 
			'Slug', 
			'Title', 
			'Image',
			'Description',
			'Is Show Menu?',
			'Is Active?',
			'Created At',
			'Updated At'
		];
	}
}