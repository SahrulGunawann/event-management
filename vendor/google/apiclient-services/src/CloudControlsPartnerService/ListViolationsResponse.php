<?php


namespace Google\Service\CloudControlsPartnerService;

class ListViolationsResponse extends \Google\Collection
{
  protected $collection_key = 'violations';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $violationsType = Violation::class;
  protected $violationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
  
  public function setViolations($violations)
  {
    $this->violations = $violations;
  }
  
  public function getViolations()
  {
    return $this->violations;
  }
}


class_alias(ListViolationsResponse::class, 'Google_Service_CloudControlsPartnerService_ListViolationsResponse');
