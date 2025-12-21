<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListNotesResponse extends \Google\Collection
{
  protected $collection_key = 'notes';
  
  public $nextPageToken;
  protected $notesType = GoogleCloudContactcenterinsightsV1Note::class;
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


class_alias(GoogleCloudContactcenterinsightsV1ListNotesResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListNotesResponse');
