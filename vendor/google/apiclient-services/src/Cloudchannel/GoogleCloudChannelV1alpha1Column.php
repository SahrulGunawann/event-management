<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1alpha1Column extends \Google\Model
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_STRING = 'STRING';
  
  public const DATA_TYPE_INT = 'INT';
  
  public const DATA_TYPE_DECIMAL = 'DECIMAL';
  
  public const DATA_TYPE_MONEY = 'MONEY';
  
  public const DATA_TYPE_DATE = 'DATE';
  
  public const DATA_TYPE_DATE_TIME = 'DATE_TIME';
  
  public $columnId;
  
  public $dataType;
  
  public $displayName;

  
  public function setColumnId($columnId)
  {
    $this->columnId = $columnId;
  }
  
  public function getColumnId()
  {
    return $this->columnId;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudChannelV1alpha1Column::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1alpha1Column');
