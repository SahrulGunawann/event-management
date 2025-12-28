<?php


namespace Google\Service\ContainerAnalysis;

class BatchCreateNotesRequest extends \Google\Model
{
  protected $notesType = Note::class;
  protected $notesDataType = 'map';

  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
}


class_alias(BatchCreateNotesRequest::class, 'Google_Service_ContainerAnalysis_BatchCreateNotesRequest');
