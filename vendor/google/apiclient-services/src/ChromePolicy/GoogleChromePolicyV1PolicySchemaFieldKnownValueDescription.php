<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1PolicySchemaFieldKnownValueDescription extends \Google\Model
{
  
  public $description;
  
  public $value;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleChromePolicyV1PolicySchemaFieldKnownValueDescription::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1PolicySchemaFieldKnownValueDescription');
