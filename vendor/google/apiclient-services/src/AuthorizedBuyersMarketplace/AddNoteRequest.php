<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class AddNoteRequest extends \Google\Model
{
  protected $noteType = Note::class;
  protected $noteDataType = '';

  
  public function setNote(Note $note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
}


class_alias(AddNoteRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_AddNoteRequest');
