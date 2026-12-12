<?php
/**
 * Account Status Active (Food Service) Widget class
 *
 * @since 12.7
 *
 * @package LG-KOICA Hope TVET College
 */

namespace LG-KOICA Hope TVET College\Widget;

class FsaStatusActive extends FsaStatus
{
	function html( $value = 'active' )
	{
		return parent::html( $value );
	}
}

