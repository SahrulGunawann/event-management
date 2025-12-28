<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryBigQueryConditions extends \Google\Model
{
  
  public const TYPE_COLLECTION_BIG_QUERY_COLLECTION_UNSPECIFIED = 'BIG_QUERY_COLLECTION_UNSPECIFIED';
  
  public const TYPE_COLLECTION_BIG_QUERY_COLLECTION_ALL_TYPES = 'BIG_QUERY_COLLECTION_ALL_TYPES';
  
  public const TYPE_COLLECTION_BIG_QUERY_COLLECTION_ONLY_SUPPORTED_TYPES = 'BIG_QUERY_COLLECTION_ONLY_SUPPORTED_TYPES';
  
  public $createdAfter;
  protected $orConditionsType = GooglePrivacyDlpV2OrConditions::class;
  protected $orConditionsDataType = '';
  
  public $typeCollection;
  protected $typesType = GooglePrivacyDlpV2BigQueryTableTypes::class;
  protected $typesDataType = '';

  
  public function setCreatedAfter($createdAfter)
  {
    $this->createdAfter = $createdAfter;
  }
  
  public function getCreatedAfter()
  {
    return $this->createdAfter;
  }
  
  public function setOrConditions(GooglePrivacyDlpV2OrConditions $orConditions)
  {
    $this->orConditions = $orConditions;
  }
  
  public function getOrConditions()
  {
    return $this->orConditions;
  }
  
  public function setTypeCollection($typeCollection)
  {
    $this->typeCollection = $typeCollection;
  }
  
  public function getTypeCollection()
  {
    return $this->typeCollection;
  }
  
  public function setTypes(GooglePrivacyDlpV2BigQueryTableTypes $types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryBigQueryConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryBigQueryConditions');
