<?php


namespace Google\Service\Compute;

class RoutersListRoutePolicies extends \Google\Collection
{
  protected $collection_key = 'unreachables';
  
  public $etag;
  
  public $id;
  
  public $kind;
  
  public $nextPageToken;
  protected $resultType = RoutePolicy::class;
  protected $resultDataType = 'array';
  
  public $selfLink;
  
  public $unreachables;
  protected $warningType = RoutersListRoutePoliciesWarning::class;
  protected $warningDataType = '';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUnreachables($unreachables)
  {
    $this->unreachables = $unreachables;
  }
  
  public function getUnreachables()
  {
    return $this->unreachables;
  }
  
  public function setWarning(RoutersListRoutePoliciesWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(RoutersListRoutePolicies::class, 'Google_Service_Compute_RoutersListRoutePolicies');
