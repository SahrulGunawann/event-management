<?php


namespace Google\Service\Keep;

class ListNotesResponse extends \Google\Collection
{
  protected $collection_key = 'notes';
  
  public $nextPageToken;
  protected $notesType = Note::class;
  protected $notesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
}


class_alias(ListNotesResponse::class, 'Google_Service_Keep_ListNotesResponse');
