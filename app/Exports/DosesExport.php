<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Doses;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class DosesExport implements FromCollection, WithHeadings
{
  /**
	* @return \Illuminate\Support\Collection
	*/
	public function collection(): Collection {
		$doses = Doses::with('medication')
			->orderBy('id', 'desc')
			->get();

		return $doses->map(function ($dose) {
			return [
				'id' => $dose->id,
				'medication' => $dose->medication->name,
				'dose_title' => $dose->dose_title,
				'price_per_dose' => $dose->price_per_dose,
				'is_most_popular' => $dose->is_most_popular ? 'Yes' : 'No',
				'is_default' => $dose->is_default ? 'Yes' : 'No',
				'is_active' => $dose->status ? 'Yes' : 'No',
				'created_at' => $dose->created_at,
				'updated_at' => $dose->updated_at 
			];
		});
	}

	public function headings(): array {
		return [
			'ID', 
			'Medication', 
			'Dose Title', 
			'Dose Price',
			'Is Popular?',
			'Is Default?',
			'Is Active?',
			'Created At',
			'Updated At'
		];
	}
}