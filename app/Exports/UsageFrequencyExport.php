<?php
namespace App\Exports;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\UsageFrequency;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class UsageFrequencyExport implements FromCollection, WithHeadings {
	/**
	* @return \Illuminate\Support\Collection
	*/
	public function collection(): Collection {
		$usageFrequencies = UsageFrequency::with('dose.medication')
			->orderBy('id', 'desc')
			->get();

		return $usageFrequencies->map(function ($usage) {
			return [
				'id' => $usage->id,
				'medication' => $usage->dose->medication->name,
				'dose' => $usage->dose->dose_title,
				'frequency' => $usage->frequency,
				'frequency_times' => $usage->frequency_times,
				'type' => $usage->type,
				'refill' => $usage->refill,
				'quantity' => $usage->quantity,
				'direction' => $usage->direction,
				'is_popular' => $usage->is_most_popular ? 'Yes' : 'No',
				'is_default' => $usage->is_default ? 'Yes' : 'No',
				'is_active' => $usage->status ? 'Yes' : 'No',
				'created_at' => $usage->created_at,
				'updated_at' => $usage->updated_at 
			];
		});
	}

	public function headings(): array {
		return [
			'ID', 
			'Medication', 
			'Dose', 
			'Frequency', 
			'Frequency Times',
			'Type',
			'Refill',
			'Quantity',
			'Direction',
			'Is Popular?',
			'Is Default?',
			'Is Active?',
			'Created At',
			'Updated At'
		];
	}
}