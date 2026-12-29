<?php
/**
 * **************************************************************************
 *    @package    plg_system_techspuur                                     **
 *    @author     Manuel Häusler <tech.spuur@quickline.ch>                 **
 *    @copyright  2026 Manuel Haeusler                                     **
 *    @license    GNU General Public License version 3 or later            **
 * **************************************************************************
 */

namespace Elfangor93\Plugin\System\Techspuur\Field;

// No direct access
\defined('_JEXEC') || die();

use Elfangor93\Plugin\System\Techspuur\Extension\TechSpuur;
use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Layout\LayoutHelper;
use Joomla\Event\DispatcherInterface;

class ExtensionsField extends FormField
{
  /**
   * The form field type.
   *
   * @var    string
   * @since  1.0.0
   */
  protected $type = 'tsextensions';

  /**
   * Hide the label when rendering the form field.
   *
   * @var    boolean
   * @since  1.0.0
   */
  protected $hiddenLabel = true;

  /**
   * Hide the description when rendering the form field.
   *
   * @var    boolean
   * @since  1.0.0
   */
  protected $hiddenDescription = false;

  /**
   * Method to get the field input markup.
   *
   * @return  string  The field input markup.
   *
   * @since   1.0.0
   */
  protected function getInput()
  {
    $dispatcher = Factory::getContainer()->get(DispatcherInterface::class);
    $plugin     = new TechSpuur($dispatcher, ['id' => 0]);
    $url        = 'https://updates.spuur.ch/extensions.xml';

    $layoutPath = JPATH_PLUGINS . '/system/techspuur/layouts';
    $local_xml  = \dirname(\dirname(__FILE__)) . '/Extension/' . basename($url);

    try
    {
      $extensions = $plugin->fetchXML($url);
    }
    catch(\Exception $e)
    {
      Factory::getApplication()->enqueueMessage(Text::_('PLG_SYSTEM_TECHSPUUR_ERROR_XML_EXTENSIONS_NICE'));

      if(is_file($local_xml))
      {
        // Load local xml instead
        $extensions = simplexml_load_file($local_xml);
      }
      else
      {
        return false;
      }
    }

    return LayoutHelper::render('extensions', $extensions, $layoutPath);
  }

  protected function getLabel()
  {
    return '';
  }
}
