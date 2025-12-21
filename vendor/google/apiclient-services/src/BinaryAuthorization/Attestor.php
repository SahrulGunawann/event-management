<?php


namespace Google\Service\BinaryAuthorization;

class Attestor extends \Google\Model
{
  
  public $description;
  
  public $etag;
  
  public $name;
  
  public $updateTime;
  protected $userOwnedGrafeasNoteType = UserOwnedGrafeasNote::class;
  protected $userOwnedGrafeasNoteDataType = '';

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserOwnedGrafeasNote(UserOwnedGrafeasNote $userOwnedGrafeasNote)
  {
    $this->userOwnedGrafeasNote = $userOwnedGrafeasNote;
  }
  
  public function getUserOwnedGrafeasNote()
  {
    return $this->userOwnedGrafeasNote;
  }
}


class_alias(Attestor::class, 'Google_Service_BinaryAuthorization_Attestor');
