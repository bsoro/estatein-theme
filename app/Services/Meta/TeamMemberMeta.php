<?php
/**
 * Team member meta box.
 *
 * @package Estatein
 */

declare( strict_types=1 );

namespace Estatein\Services\Meta;

/**
 * Role and contact fields for `team_member`.
 */
final class TeamMemberMeta extends MetaBox {

	/**
	 * {@inheritDoc}
	 */
	protected function id(): string {
		return 'estatein_team_member_details';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function title(): string {
		return __( 'Team Member Details', 'estatein' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function post_types(): array {
		return array( 'team_member' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function fields(): array {
		return array(
			'role'        => array(
				'label'       => __( 'Role / Position', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'E.g. "Founder", "Chief Real Estate Officer".', 'estatein' ),
			),
			'profile_url' => array(
				'label'       => __( 'Social profile URL', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'Link for the badge on the photo (e.g. Twitter/X profile).', 'estatein' ),
			),
			'email'       => array(
				'label'       => __( 'Email address', 'estatein' ),
				'type'        => 'text',
				'description' => __( 'Target for the "Say Hello" mini form.', 'estatein' ),
			),
		);
	}
}
