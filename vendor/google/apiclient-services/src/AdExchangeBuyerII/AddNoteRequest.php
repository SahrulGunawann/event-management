<?php


namespace Google\Service\AdExchangeBuyerII;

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


class_alias(AddNoteRequest::class, 'Google_Service_AdExchangeBuyerII_AddNoteRequest');
