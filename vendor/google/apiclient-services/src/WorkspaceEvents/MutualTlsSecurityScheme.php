<?php


namespace Google\Service\WorkspaceEvents;

class MutualTlsSecurityScheme extends \Google\Model
{
  
  public $description;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
}


class_alias(MutualTlsSecurityScheme::class, 'Google_Service_WorkspaceEvents_MutualTlsSecurityScheme');
