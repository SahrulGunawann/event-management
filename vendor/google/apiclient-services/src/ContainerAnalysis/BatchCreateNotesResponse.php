<?php


namespace Google\Service\ContainerAnalysis;

class BatchCreateNotesResponse extends \Google\Collection
{
  protected $collection_key = 'notes';
  protected $notesType = Note::class;
  protected $notesDataType = 'array';

  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
}


class_alias(BatchCreateNotesResponse::class, 'Google_Service_ContainerAnalysis_BatchCreateNotesResponse');
