<?php


namespace Google\Service\CloudHealthcare;

class FhirConfig extends \Google\Collection
{
  protected $collection_key = 'fieldMetadataList';
  
  public $defaultKeepExtensions;
  protected $fieldMetadataListType = FieldMetadata::class;
  protected $fieldMetadataListDataType = 'array';

  
  public function setDefaultKeepExtensions($defaultKeepExtensions)
  {
    $this->defaultKeepExtensions = $defaultKeepExtensions;
  }
  
  public function getDefaultKeepExtensions()
  {
    return $this->defaultKeepExtensions;
  }
  
  public function setFieldMetadataList($fieldMetadataList)
  {
    $this->fieldMetadataList = $fieldMetadataList;
  }
  
  public function getFieldMetadataList()
  {
    return $this->fieldMetadataList;
  }
}


class_alias(FhirConfig::class, 'Google_Service_CloudHealthcare_FhirConfig');
