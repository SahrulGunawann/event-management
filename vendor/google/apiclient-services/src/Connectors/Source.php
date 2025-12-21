<?php


namespace Google\Service\Connectors;

class Source extends \Google\Model
{
  
  public $fieldId;
  
  public $sourceType;

  
  public function setFieldId($fieldId)
  {
    $this->fieldId = $fieldId;
  }
  
  public function getFieldId()
  {
    return $this->fieldId;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(Source::class, 'Google_Service_Connectors_Source');
