<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1SerializedTaxonomy extends \Google\Collection
{
  protected $collection_key = 'policyTags';
  
  public $activatedPolicyTypes;
  
  public $description;
  
  public $displayName;
  protected $policyTagsType = GoogleCloudDatacatalogV1SerializedPolicyTag::class;
  protected $policyTagsDataType = 'array';

  
  public function setActivatedPolicyTypes($activatedPolicyTypes)
  {
    $this->activatedPolicyTypes = $activatedPolicyTypes;
  }
  
  public function getActivatedPolicyTypes()
  {
    return $this->activatedPolicyTypes;
  }
  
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
  
  public function setPolicyTags($policyTags)
  {
    $this->policyTags = $policyTags;
  }
  
  public function getPolicyTags()
  {
    return $this->policyTags;
  }
}


class_alias(GoogleCloudDatacatalogV1SerializedTaxonomy::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1SerializedTaxonomy');
