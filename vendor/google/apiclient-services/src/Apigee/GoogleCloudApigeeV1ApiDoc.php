<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ApiDoc extends \Google\Collection
{
  protected $collection_key = 'categoryIds';
  
  public $anonAllowed;
  
  public $apiProductName;
  
  public $categoryIds;
  
  public $description;
  
  public $edgeAPIProductName;
  
  public $graphqlEndpointUrl;
  
  public $graphqlSchema;
  
  public $graphqlSchemaDisplayName;
  
  public $id;
  
  public $imageUrl;
  
  public $modified;
  
  public $published;
  
  public $requireCallbackUrl;
  
  public $siteId;
  
  public $specId;
  
  public $title;
  
  public $visibility;

  
  public function setAnonAllowed($anonAllowed)
  {
    $this->anonAllowed = $anonAllowed;
  }
  
  public function getAnonAllowed()
  {
    return $this->anonAllowed;
  }
  
  public function setApiProductName($apiProductName)
  {
    $this->apiProductName = $apiProductName;
  }
  
  public function getApiProductName()
  {
    return $this->apiProductName;
  }
  
  public function setCategoryIds($categoryIds)
  {
    $this->categoryIds = $categoryIds;
  }
  
  public function getCategoryIds()
  {
    return $this->categoryIds;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEdgeAPIProductName($edgeAPIProductName)
  {
    $this->edgeAPIProductName = $edgeAPIProductName;
  }
  
  public function getEdgeAPIProductName()
  {
    return $this->edgeAPIProductName;
  }
  
  public function setGraphqlEndpointUrl($graphqlEndpointUrl)
  {
    $this->graphqlEndpointUrl = $graphqlEndpointUrl;
  }
  
  public function getGraphqlEndpointUrl()
  {
    return $this->graphqlEndpointUrl;
  }
  
  public function setGraphqlSchema($graphqlSchema)
  {
    $this->graphqlSchema = $graphqlSchema;
  }
  
  public function getGraphqlSchema()
  {
    return $this->graphqlSchema;
  }
  
  public function setGraphqlSchemaDisplayName($graphqlSchemaDisplayName)
  {
    $this->graphqlSchemaDisplayName = $graphqlSchemaDisplayName;
  }
  
  public function getGraphqlSchemaDisplayName()
  {
    return $this->graphqlSchemaDisplayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setModified($modified)
  {
    $this->modified = $modified;
  }
  
  public function getModified()
  {
    return $this->modified;
  }
  
  public function setPublished($published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setRequireCallbackUrl($requireCallbackUrl)
  {
    $this->requireCallbackUrl = $requireCallbackUrl;
  }
  
  public function getRequireCallbackUrl()
  {
    return $this->requireCallbackUrl;
  }
  
  public function setSiteId($siteId)
  {
    $this->siteId = $siteId;
  }
  
  public function getSiteId()
  {
    return $this->siteId;
  }
  
  public function setSpecId($specId)
  {
    $this->specId = $specId;
  }
  
  public function getSpecId()
  {
    return $this->specId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(GoogleCloudApigeeV1ApiDoc::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ApiDoc');
