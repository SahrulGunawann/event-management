<?php


namespace Google\Service\PeopleService;

class FieldMetadata extends \Google\Model
{
  
  public $primary;
  protected $sourceType = Source::class;
  protected $sourceDataType = '';
  
  public $sourcePrimary;
  
  public $verified;

  
  public function setPrimary($primary)
  {
    $this->primary = $primary;
  }
  
  public function getPrimary()
  {
    return $this->primary;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSourcePrimary($sourcePrimary)
  {
    $this->sourcePrimary = $sourcePrimary;
  }
  
  public function getSourcePrimary()
  {
    return $this->sourcePrimary;
  }
  
  public function setVerified($verified)
  {
    $this->verified = $verified;
  }
  
  public function getVerified()
  {
    return $this->verified;
  }
}


class_alias(FieldMetadata::class, 'Google_Service_PeopleService_FieldMetadata');
