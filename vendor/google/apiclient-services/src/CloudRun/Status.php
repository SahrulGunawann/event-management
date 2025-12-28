<?php


namespace Google\Service\CloudRun;

class Status extends \Google\Model
{
  
  public $code;
  protected $detailsType = StatusDetails::class;
  protected $detailsDataType = '';
  
  public $message;
  protected $metadataType = ListMeta::class;
  protected $metadataDataType = '';
  
  public $reason;
  
  public $status;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setDetails(StatusDetails $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setMetadata(ListMeta $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Status::class, 'Google_Service_CloudRun_Status');
