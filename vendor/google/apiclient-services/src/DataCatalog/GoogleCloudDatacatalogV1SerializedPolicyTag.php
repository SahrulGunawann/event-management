<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1SerializedPolicyTag extends \Google\Collection
{
  protected $collection_key = 'childPolicyTags';
  protected $childPolicyTagsType = GoogleCloudDatacatalogV1SerializedPolicyTag::class;
  protected $childPolicyTagsDataType = 'array';
  
  public $description;
  
  public $displayName;
  
  public $policyTag;

  
  public function setChildPolicyTags($childPolicyTags)
  {
    $this->childPolicyTags = $childPolicyTags;
  }
  
  public function getChildPolicyTags()
  {
    return $this->childPolicyTags;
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
  
  public function setPolicyTag($policyTag)
  {
    $this->policyTag = $policyTag;
  }
  
  public function getPolicyTag()
  {
    return $this->policyTag;
  }
}


class_alias(GoogleCloudDatacatalogV1SerializedPolicyTag::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1SerializedPolicyTag');
