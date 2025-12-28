<?php


namespace Google\Service\DriveActivity;

class ApplicationReference extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED_REFERENCE_TYPE = 'UNSPECIFIED_REFERENCE_TYPE';
  
  public const TYPE_LINK = 'LINK';
  
  public const TYPE_DISCUSS = 'DISCUSS';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ApplicationReference::class, 'Google_Service_DriveActivity_ApplicationReference');
