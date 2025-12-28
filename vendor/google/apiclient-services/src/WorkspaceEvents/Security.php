<?php


namespace Google\Service\WorkspaceEvents;

class Security extends \Google\Model
{
  protected $schemesType = StringList::class;
  protected $schemesDataType = 'map';

  
  public function setSchemes($schemes)
  {
    $this->schemes = $schemes;
  }
  
  public function getSchemes()
  {
    return $this->schemes;
  }
}


class_alias(Security::class, 'Google_Service_WorkspaceEvents_Security');
