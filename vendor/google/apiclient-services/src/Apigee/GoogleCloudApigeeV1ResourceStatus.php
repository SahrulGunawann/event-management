<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ResourceStatus extends \Google\Collection
{
  protected $collection_key = 'revisions';
  
  public $resource;
  protected $revisionsType = GoogleCloudApigeeV1RevisionStatus::class;
  protected $revisionsDataType = 'array';
  
  public $totalReplicas;
  
  public $uid;

  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setRevisions($revisions)
  {
    $this->revisions = $revisions;
  }
  
  public function getRevisions()
  {
    return $this->revisions;
  }
  
  public function setTotalReplicas($totalReplicas)
  {
    $this->totalReplicas = $totalReplicas;
  }
  
  public function getTotalReplicas()
  {
    return $this->totalReplicas;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(GoogleCloudApigeeV1ResourceStatus::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ResourceStatus');
