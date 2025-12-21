<?php


namespace Google\Service\OSConfig;

class ListPatchDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'patchDeployments';
  
  public $nextPageToken;
  protected $patchDeploymentsType = PatchDeployment::class;
  protected $patchDeploymentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPatchDeployments($patchDeployments)
  {
    $this->patchDeployments = $patchDeployments;
  }
  
  public function getPatchDeployments()
  {
    return $this->patchDeployments;
  }
}


class_alias(ListPatchDeploymentsResponse::class, 'Google_Service_OSConfig_ListPatchDeploymentsResponse');
