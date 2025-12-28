<?php


namespace Google\Service\Testing;

class MatrixErrorDetail extends \Google\Model
{
  
  public $message;
  
  public $reason;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(MatrixErrorDetail::class, 'Google_Service_Testing_MatrixErrorDetail');
