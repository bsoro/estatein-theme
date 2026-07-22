<?php
/**
 * Property extras meta box (repeaters).
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

/**
 * Key features checklist and the four pricing-detail fee tables
 * from the Property Details design.
 */
final class PropertyExtrasMeta extends RepeaterMetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_property_extras';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Key Features & Pricing Details', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'property' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function groups(): array {
		$fee_columns = array(
			'label'  => __( 'Item', 'estatein' ),
			'amount' => __( 'Amount', 'estatein' ),
			'note'   => __( 'Note', 'estatein' ),
		);

		return array(
			'key_features'     => array(
				'label'   => __( 'Key Features and Amenities', 'estatein' ),
				'columns' => array( 'text' => __( 'Feature', 'estatein' ) ),
			),
			'additional_fees'  => array(
				'label'   => __( 'Additional Fees', 'estatein' ),
				'columns' => $fee_columns,
			),
			'monthly_costs'    => array(
				'label'   => __( 'Monthly Costs', 'estatein' ),
				'columns' => $fee_columns,
			),
			'initial_costs'    => array(
				'label'   => __( 'Total Initial Costs', 'estatein' ),
				'columns' => $fee_columns,
			),
			'monthly_expenses' => array(
				'label'   => __( 'Monthly Expenses', 'estatein' ),
				'columns' => $fee_columns,
			),
		);
	}
}
