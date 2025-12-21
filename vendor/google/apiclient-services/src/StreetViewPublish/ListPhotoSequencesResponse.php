<?php


namespace Google\Service\StreetViewPublish;

class ListPhotoSequencesResponse extends \Google\Collection
{
  protected $collection_key = 'photoSequences';
  
  public $nextPageToken;
  protected $photoSequencesType = Operation::class;
  protected $photoSequencesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPhotoSequences($photoSequences)
  {
    $this->photoSequences = $photoSequences;
  }
  
  public function getPhotoSequences()
  {
    return $this->photoSequences;
  }
}


class_alias(ListPhotoSequencesResponse::class, 'Google_Service_StreetViewPublish_ListPhotoSequencesResponse');
