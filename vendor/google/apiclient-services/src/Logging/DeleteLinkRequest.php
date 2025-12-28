<?php


namespace Google\Service\Logging;

class DeleteLinkRequest extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(DeleteLinkRequest::class, 'Google_Service_Logging_DeleteLinkRequest');
