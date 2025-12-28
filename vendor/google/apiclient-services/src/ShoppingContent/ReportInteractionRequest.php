<?php


namespace Google\Service\ShoppingContent;

class ReportInteractionRequest extends \Google\Model
{
  
  public const INTERACTION_TYPE_INTERACTION_TYPE_UNSPECIFIED = 'INTERACTION_TYPE_UNSPECIFIED';
  
  public const INTERACTION_TYPE_INTERACTION_DISMISS = 'INTERACTION_DISMISS';
  
  public const INTERACTION_TYPE_INTERACTION_CLICK = 'INTERACTION_CLICK';
  
  public $interactionType;
  
  public $responseToken;
  
  public $subtype;
  
  public $type;

  
  public function setInteractionType($interactionType)
  {
    $this->interactionType = $interactionType;
  }
  
  public function getInteractionType()
  {
    return $this->interactionType;
  }
  
  public function setResponseToken($responseToken)
  {
    $this->responseToken = $responseToken;
  }
  
  public function getResponseToken()
  {
    return $this->responseToken;
  }
  
  public function setSubtype($subtype)
  {
    $this->subtype = $subtype;
  }
  
  public function getSubtype()
  {
    return $this->subtype;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ReportInteractionRequest::class, 'Google_Service_ShoppingContent_ReportInteractionRequest');
