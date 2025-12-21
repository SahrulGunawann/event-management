<?php


namespace Google\Service\DriveActivity;

class Move extends \Google\Collection
{
  protected $collection_key = 'removedParents';
  protected $addedParentsType = TargetReference::class;
  protected $addedParentsDataType = 'array';
  protected $removedParentsType = TargetReference::class;
  protected $removedParentsDataType = 'array';

  
  public function setAddedParents($addedParents)
  {
    $this->addedParents = $addedParents;
  }
  
  public function getAddedParents()
  {
    return $this->addedParents;
  }
  
  public function setRemovedParents($removedParents)
  {
    $this->removedParents = $removedParents;
  }
  
  public function getRemovedParents()
  {
    return $this->removedParents;
  }
}


class_alias(Move::class, 'Google_Service_DriveActivity_Move');
