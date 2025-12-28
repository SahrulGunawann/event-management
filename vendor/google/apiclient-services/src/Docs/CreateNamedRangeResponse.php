<?php


namespace Google\Service\Docs;

class CreateNamedRangeResponse extends \Google\Model
{
  
  public $namedRangeId;

  
  public function setNamedRangeId($namedRangeId)
  {
    $this->namedRangeId = $namedRangeId;
  }
  
  public function getNamedRangeId()
  {
    return $this->namedRangeId;
  }
}


class_alias(CreateNamedRangeResponse::class, 'Google_Service_Docs_CreateNamedRangeResponse');
