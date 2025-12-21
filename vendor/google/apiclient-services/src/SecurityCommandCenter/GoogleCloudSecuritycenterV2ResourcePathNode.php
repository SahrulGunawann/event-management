<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ResourcePathNode extends \Google\Model
{
  
  public const NODE_TYPE_RESOURCE_PATH_NODE_TYPE_UNSPECIFIED = 'RESOURCE_PATH_NODE_TYPE_UNSPECIFIED';
  
  public const NODE_TYPE_GCP_ORGANIZATION = 'GCP_ORGANIZATION';
  
  public const NODE_TYPE_GCP_FOLDER = 'GCP_FOLDER';
  
  public const NODE_TYPE_GCP_PROJECT = 'GCP_PROJECT';
  
  public const NODE_TYPE_AWS_ORGANIZATION = 'AWS_ORGANIZATION';
  
  public const NODE_TYPE_AWS_ORGANIZATIONAL_UNIT = 'AWS_ORGANIZATIONAL_UNIT';
  
  public const NODE_TYPE_AWS_ACCOUNT = 'AWS_ACCOUNT';
  
  public const NODE_TYPE_AZURE_MANAGEMENT_GROUP = 'AZURE_MANAGEMENT_GROUP';
  
  public const NODE_TYPE_AZURE_SUBSCRIPTION = 'AZURE_SUBSCRIPTION';
  
  public const NODE_TYPE_AZURE_RESOURCE_GROUP = 'AZURE_RESOURCE_GROUP';
  
  public $displayName;
  
  public $id;
  
  public $nodeType;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
}


class_alias(GoogleCloudSecuritycenterV2ResourcePathNode::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ResourcePathNode');
