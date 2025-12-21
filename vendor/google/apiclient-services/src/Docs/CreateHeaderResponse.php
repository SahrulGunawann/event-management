<?php


namespace Google\Service\Docs;

class CreateHeaderResponse extends \Google\Model
{
  
  public $headerId;

  
  public function setHeaderId($headerId)
  {
    $this->headerId = $headerId;
  }
  
  public function getHeaderId()
  {
    return $this->headerId;
  }
}


class_alias(CreateHeaderResponse::class, 'Google_Service_Docs_CreateHeaderResponse');
