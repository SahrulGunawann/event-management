<?php


namespace Google\Service\Bigquery;

class DatasetAccessEntryTargetTypes extends \Google\Model
{
  
  public $targetType;

  
  public function setTargetType($targetType)
  {
    $this->targetType = $targetType;
  }
  
  public function getTargetType()
  {
    return $this->targetType;
  }
}


class_alias(DatasetAccessEntryTargetTypes::class, 'Google_Service_Bigquery_DatasetAccessEntryTargetTypes');
