<?php


namespace Google\Service\Drive;

class ReviewerResponse extends \Google\Model
{
  
  public const RESPONSE_RESPONSE_UNSPECIFIED = 'RESPONSE_UNSPECIFIED';
  
  public const RESPONSE_NO_RESPONSE = 'NO_RESPONSE';
  
  public const RESPONSE_APPROVED = 'APPROVED';
  
  public const RESPONSE_DECLINED = 'DECLINED';
  
  public $kind;
  
  public $response;
  protected $reviewerType = User::class;
  protected $reviewerDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResponse($response)
  {
    $this->response = $response;
  }
  
  public function getResponse()
  {
    return $this->response;
  }
  
  public function setReviewer(User $reviewer)
  {
    $this->reviewer = $reviewer;
  }
  
  public function getReviewer()
  {
    return $this->reviewer;
  }
}


class_alias(ReviewerResponse::class, 'Google_Service_Drive_ReviewerResponse');
