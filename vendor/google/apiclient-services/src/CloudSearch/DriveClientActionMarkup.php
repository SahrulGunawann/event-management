<?php


namespace Google\Service\CloudSearch;

class DriveClientActionMarkup extends \Google\Model
{
  protected $requestFileScopeType = RequestFileScope::class;
  protected $requestFileScopeDataType = '';

  
  public function setRequestFileScope(RequestFileScope $requestFileScope)
  {
    $this->requestFileScope = $requestFileScope;
  }
  
  public function getRequestFileScope()
  {
    return $this->requestFileScope;
  }
}


class_alias(DriveClientActionMarkup::class, 'Google_Service_CloudSearch_DriveClientActionMarkup');
