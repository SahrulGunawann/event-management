<?php


namespace Google\Service\Sheets;

class DimensionProperties extends \Google\Collection
{
  protected $collection_key = 'developerMetadata';
  protected $dataSourceColumnReferenceType = DataSourceColumnReference::class;
  protected $dataSourceColumnReferenceDataType = '';
  protected $developerMetadataType = DeveloperMetadata::class;
  protected $developerMetadataDataType = 'array';
  
  public $hiddenByFilter;
  
  public $hiddenByUser;
  
  public $pixelSize;

  
  public function setDataSourceColumnReference(DataSourceColumnReference $dataSourceColumnReference)
  {
    $this->dataSourceColumnReference = $dataSourceColumnReference;
  }
  
  public function getDataSourceColumnReference()
  {
    return $this->dataSourceColumnReference;
  }
  
  public function setDeveloperMetadata($developerMetadata)
  {
    $this->developerMetadata = $developerMetadata;
  }
  
  public function getDeveloperMetadata()
  {
    return $this->developerMetadata;
  }
  
  public function setHiddenByFilter($hiddenByFilter)
  {
    $this->hiddenByFilter = $hiddenByFilter;
  }
  
  public function getHiddenByFilter()
  {
    return $this->hiddenByFilter;
  }
  
  public function setHiddenByUser($hiddenByUser)
  {
    $this->hiddenByUser = $hiddenByUser;
  }
  
  public function getHiddenByUser()
  {
    return $this->hiddenByUser;
  }
  
  public function setPixelSize($pixelSize)
  {
    $this->pixelSize = $pixelSize;
  }
  
  public function getPixelSize()
  {
    return $this->pixelSize;
  }
}


class_alias(DimensionProperties::class, 'Google_Service_Sheets_DimensionProperties');
