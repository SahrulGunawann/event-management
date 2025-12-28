<?php


namespace Google\Service\Docs;

class CreateFootnoteResponse extends \Google\Model
{
  
  public $footnoteId;

  
  public function setFootnoteId($footnoteId)
  {
    $this->footnoteId = $footnoteId;
  }
  
  public function getFootnoteId()
  {
    return $this->footnoteId;
  }
}


class_alias(CreateFootnoteResponse::class, 'Google_Service_Docs_CreateFootnoteResponse');
