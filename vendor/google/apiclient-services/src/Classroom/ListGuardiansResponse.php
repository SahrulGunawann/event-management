<?php


namespace Google\Service\Classroom;

class ListGuardiansResponse extends \Google\Collection
{
  protected $collection_key = 'guardians';
  protected $guardiansType = Guardian::class;
  protected $guardiansDataType = 'array';
  
  public $nextPageToken;

  
  public function setGuardians($guardians)
  {
    $this->guardians = $guardians;
  }
  
  public function getGuardians()
  {
    return $this->guardians;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListGuardiansResponse::class, 'Google_Service_Classroom_ListGuardiansResponse');
