<?php


namespace Google\Service\StreetViewPublish;

class Connection extends \Google\Model
{
  protected $targetType = PhotoId::class;
  protected $targetDataType = '';

  
  public function setTarget(PhotoId $target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(Connection::class, 'Google_Service_StreetViewPublish_Connection');
