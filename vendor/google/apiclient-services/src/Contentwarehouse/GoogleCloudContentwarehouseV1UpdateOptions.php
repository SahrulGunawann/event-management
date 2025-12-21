<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1UpdateOptions extends \Google\Model
{
  
  public const UPDATE_TYPE_UPDATE_TYPE_UNSPECIFIED = 'UPDATE_TYPE_UNSPECIFIED';
  
  public const UPDATE_TYPE_UPDATE_TYPE_REPLACE = 'UPDATE_TYPE_REPLACE';
  
  public const UPDATE_TYPE_UPDATE_TYPE_MERGE = 'UPDATE_TYPE_MERGE';
  
  public const UPDATE_TYPE_UPDATE_TYPE_INSERT_PROPERTIES_BY_NAMES = 'UPDATE_TYPE_INSERT_PROPERTIES_BY_NAMES';
  
  public const UPDATE_TYPE_UPDATE_TYPE_REPLACE_PROPERTIES_BY_NAMES = 'UPDATE_TYPE_REPLACE_PROPERTIES_BY_NAMES';
  
  public const UPDATE_TYPE_UPDATE_TYPE_DELETE_PROPERTIES_BY_NAMES = 'UPDATE_TYPE_DELETE_PROPERTIES_BY_NAMES';
  
  public const UPDATE_TYPE_UPDATE_TYPE_MERGE_AND_REPLACE_OR_INSERT_PROPERTIES_BY_NAMES = 'UPDATE_TYPE_MERGE_AND_REPLACE_OR_INSERT_PROPERTIES_BY_NAMES';
  protected $mergeFieldsOptionsType = GoogleCloudContentwarehouseV1MergeFieldsOptions::class;
  protected $mergeFieldsOptionsDataType = '';
  
  public $updateMask;
  
  public $updateType;

  
  public function setMergeFieldsOptions(GoogleCloudContentwarehouseV1MergeFieldsOptions $mergeFieldsOptions)
  {
    $this->mergeFieldsOptions = $mergeFieldsOptions;
  }
  
  public function getMergeFieldsOptions()
  {
    return $this->mergeFieldsOptions;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
  
  public function setUpdateType($updateType)
  {
    $this->updateType = $updateType;
  }
  
  public function getUpdateType()
  {
    return $this->updateType;
  }
}


class_alias(GoogleCloudContentwarehouseV1UpdateOptions::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1UpdateOptions');
