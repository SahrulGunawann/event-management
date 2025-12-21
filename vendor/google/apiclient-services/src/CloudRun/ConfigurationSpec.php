<?php


namespace Google\Service\CloudRun;

class ConfigurationSpec extends \Google\Model
{
  protected $templateType = RevisionTemplate::class;
  protected $templateDataType = '';

  
  public function setTemplate(RevisionTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
}


class_alias(ConfigurationSpec::class, 'Google_Service_CloudRun_ConfigurationSpec');
