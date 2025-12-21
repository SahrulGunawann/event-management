<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DocumentQuery extends \Google\Collection
{
  protected $collection_key = 'timeFilters';
  
  public $customPropertyFilter;
  protected $customWeightsMetadataType = GoogleCloudContentwarehouseV1CustomWeightsMetadata::class;
  protected $customWeightsMetadataDataType = '';
  
  public $documentCreatorFilter;
  
  public $documentNameFilter;
  
  public $documentSchemaNames;
  protected $fileTypeFilterType = GoogleCloudContentwarehouseV1FileTypeFilter::class;
  protected $fileTypeFilterDataType = '';
  
  public $folderNameFilter;
  
  public $isNlQuery;
  protected $propertyFilterType = GoogleCloudContentwarehouseV1PropertyFilter::class;
  protected $propertyFilterDataType = 'array';
  
  public $query;
  
  public $queryContext;
  protected $timeFiltersType = GoogleCloudContentwarehouseV1TimeFilter::class;
  protected $timeFiltersDataType = 'array';

  
  public function setCustomPropertyFilter($customPropertyFilter)
  {
    $this->customPropertyFilter = $customPropertyFilter;
  }
  
  public function getCustomPropertyFilter()
  {
    return $this->customPropertyFilter;
  }
  
  public function setCustomWeightsMetadata(GoogleCloudContentwarehouseV1CustomWeightsMetadata $customWeightsMetadata)
  {
    $this->customWeightsMetadata = $customWeightsMetadata;
  }
  
  public function getCustomWeightsMetadata()
  {
    return $this->customWeightsMetadata;
  }
  
  public function setDocumentCreatorFilter($documentCreatorFilter)
  {
    $this->documentCreatorFilter = $documentCreatorFilter;
  }
  
  public function getDocumentCreatorFilter()
  {
    return $this->documentCreatorFilter;
  }
  
  public function setDocumentNameFilter($documentNameFilter)
  {
    $this->documentNameFilter = $documentNameFilter;
  }
  
  public function getDocumentNameFilter()
  {
    return $this->documentNameFilter;
  }
  
  public function setDocumentSchemaNames($documentSchemaNames)
  {
    $this->documentSchemaNames = $documentSchemaNames;
  }
  
  public function getDocumentSchemaNames()
  {
    return $this->documentSchemaNames;
  }
  
  public function setFileTypeFilter(GoogleCloudContentwarehouseV1FileTypeFilter $fileTypeFilter)
  {
    $this->fileTypeFilter = $fileTypeFilter;
  }
  
  public function getFileTypeFilter()
  {
    return $this->fileTypeFilter;
  }
  
  public function setFolderNameFilter($folderNameFilter)
  {
    $this->folderNameFilter = $folderNameFilter;
  }
  
  public function getFolderNameFilter()
  {
    return $this->folderNameFilter;
  }
  
  public function setIsNlQuery($isNlQuery)
  {
    $this->isNlQuery = $isNlQuery;
  }
  
  public function getIsNlQuery()
  {
    return $this->isNlQuery;
  }
  
  public function setPropertyFilter($propertyFilter)
  {
    $this->propertyFilter = $propertyFilter;
  }
  
  public function getPropertyFilter()
  {
    return $this->propertyFilter;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQueryContext($queryContext)
  {
    $this->queryContext = $queryContext;
  }
  
  public function getQueryContext()
  {
    return $this->queryContext;
  }
  
  public function setTimeFilters($timeFilters)
  {
    $this->timeFilters = $timeFilters;
  }
  
  public function getTimeFilters()
  {
    return $this->timeFilters;
  }
}


class_alias(GoogleCloudContentwarehouseV1DocumentQuery::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DocumentQuery');
