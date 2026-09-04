<?php
/**
* @package		lib_rjuser
* @copyright	Copyright (C) 2022-2024 RJCreations. All rights reserved.
* @license		GNU General Public License version 3 or later; see LICENSE.txt
* @since		1.4.0
*/
namespace RJCreations\Library\Fields;

defined('JPATH_BASE') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Form\Field\UsergrouplistField;

class OptGroupListField extends UsergrouplistField
{
	protected $type = 'OptGroupList';

	// Just adds an option so NO usergroup can be selected
	protected function getOptions ()
	{
		$opts = parent::getOptions();
		array_unshift($opts, (object)['text'=>Text::_('JSELECT'),'value'=>'','level'=>0]);
		return $opts;
	}

}
