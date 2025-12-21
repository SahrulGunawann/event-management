<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1BulkDeleteConversationsRequest extends \Google\Model
{
  
  public $filter;
  
  public $force;
  
  public $maxDeleteCount;
  
  public $parent;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setMaxDeleteCount($maxDeleteCount)
  {
    $this->maxDeleteCount = $maxDeleteCount;
  }
  
  public function getMaxDeleteCount()
  {
    return $this->maxDeleteCount;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1BulkDeleteConversationsRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1BulkDeleteConversationsRequest');
