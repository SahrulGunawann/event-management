<?php


namespace Google\Service\CloudHealthcare;

class VersionSource extends \Google\Model
{
  
  public $mshField;
  
  public $value;

  
  public function setMshField($mshField)
  {
    $this->mshField = $mshField;
  }
  
  public function getMshField()
  {
    return $this->mshField;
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


class_alias(VersionSource::class, 'Google_Service_CloudHealthcare_VersionSource');
