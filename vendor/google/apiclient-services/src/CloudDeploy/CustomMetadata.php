<?php


namespace Google\Service\CloudDeploy;

class CustomMetadata extends \Google\Model
{
  
  public $values;

  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(CustomMetadata::class, 'Google_Service_CloudDeploy_CustomMetadata');
