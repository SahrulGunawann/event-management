<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1SearchCatalogResult extends \Google\Model
{
  
  public const INTEGRATED_SYSTEM_INTEGRATED_SYSTEM_UNSPECIFIED = 'INTEGRATED_SYSTEM_UNSPECIFIED';
  
  public const INTEGRATED_SYSTEM_BIGQUERY = 'BIGQUERY';
  
  public const INTEGRATED_SYSTEM_CLOUD_PUBSUB = 'CLOUD_PUBSUB';
  
  public const INTEGRATED_SYSTEM_DATAPROC_METASTORE = 'DATAPROC_METASTORE';
  
  public const INTEGRATED_SYSTEM_DATAPLEX = 'DATAPLEX';
  
  public const INTEGRATED_SYSTEM_CLOUD_SPANNER = 'CLOUD_SPANNER';
  
  public const INTEGRATED_SYSTEM_CLOUD_BIGTABLE = 'CLOUD_BIGTABLE';
  
  public const INTEGRATED_SYSTEM_CLOUD_SQL = 'CLOUD_SQL';
  
  public const INTEGRATED_SYSTEM_LOOKER = 'LOOKER';
  
  public const INTEGRATED_SYSTEM_VERTEX_AI = 'VERTEX_AI';
  
  public const SEARCH_RESULT_TYPE_SEARCH_RESULT_TYPE_UNSPECIFIED = 'SEARCH_RESULT_TYPE_UNSPECIFIED';
  
  public const SEARCH_RESULT_TYPE_ENTRY = 'ENTRY';
  
  public const SEARCH_RESULT_TYPE_TAG_TEMPLATE = 'TAG_TEMPLATE';
  
  public const SEARCH_RESULT_TYPE_ENTRY_GROUP = 'ENTRY_GROUP';
  
  public $description;
  
  public $displayName;
  
  public $fullyQualifiedName;
  
  public $integratedSystem;
  
  public $linkedResource;
  
  public $modifyTime;
  
  public $relativeResourceName;
  
  public $searchResultSubtype;
  
  public $searchResultType;
  
  public $userSpecifiedSystem;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFullyQualifiedName($fullyQualifiedName)
  {
    $this->fullyQualifiedName = $fullyQualifiedName;
  }
  
  public function getFullyQualifiedName()
  {
    return $this->fullyQualifiedName;
  }
  
  public function setIntegratedSystem($integratedSystem)
  {
    $this->integratedSystem = $integratedSystem;
  }
  
  public function getIntegratedSystem()
  {
    return $this->integratedSystem;
  }
  
  public function setLinkedResource($linkedResource)
  {
    $this->linkedResource = $linkedResource;
  }
  
  public function getLinkedResource()
  {
    return $this->linkedResource;
  }
  
  public function setModifyTime($modifyTime)
  {
    $this->modifyTime = $modifyTime;
  }
  
  public function getModifyTime()
  {
    return $this->modifyTime;
  }
  
  public function setRelativeResourceName($relativeResourceName)
  {
    $this->relativeResourceName = $relativeResourceName;
  }
  
  public function getRelativeResourceName()
  {
    return $this->relativeResourceName;
  }
  
  public function setSearchResultSubtype($searchResultSubtype)
  {
    $this->searchResultSubtype = $searchResultSubtype;
  }
  
  public function getSearchResultSubtype()
  {
    return $this->searchResultSubtype;
  }
  
  public function setSearchResultType($searchResultType)
  {
    $this->searchResultType = $searchResultType;
  }
  
  public function getSearchResultType()
  {
    return $this->searchResultType;
  }
  
  public function setUserSpecifiedSystem($userSpecifiedSystem)
  {
    $this->userSpecifiedSystem = $userSpecifiedSystem;
  }
  
  public function getUserSpecifiedSystem()
  {
    return $this->userSpecifiedSystem;
  }
}


class_alias(GoogleCloudDatacatalogV1SearchCatalogResult::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1SearchCatalogResult');
