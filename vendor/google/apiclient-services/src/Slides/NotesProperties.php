<?php


namespace Google\Service\Slides;

class NotesProperties extends \Google\Model
{
  
  public $speakerNotesObjectId;

  
  public function setSpeakerNotesObjectId($speakerNotesObjectId)
  {
    $this->speakerNotesObjectId = $speakerNotesObjectId;
  }
  
  public function getSpeakerNotesObjectId()
  {
    return $this->speakerNotesObjectId;
  }
}


class_alias(NotesProperties::class, 'Google_Service_Slides_NotesProperties');
