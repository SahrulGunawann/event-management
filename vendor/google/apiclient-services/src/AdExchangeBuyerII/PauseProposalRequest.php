<?php


namespace Google\Service\AdExchangeBuyerII;

class PauseProposalRequest extends \Google\Model
{
  
  public $reason;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(PauseProposalRequest::class, 'Google_Service_AdExchangeBuyerII_PauseProposalRequest');
