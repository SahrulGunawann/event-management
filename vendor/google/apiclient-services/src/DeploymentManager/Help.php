<?php


namespace Google\Service\DeploymentManager;

class Help extends \Google\Collection
{
  protected $collection_key = 'links';
  protected $linksType = HelpLink::class;
  protected $linksDataType = 'array';

  
  public function setLinks($links)
  {
    $this->links = $links;
  }
  
  public function getLinks()
  {
    return $this->links;
  }
}


class_alias(Help::class, 'Google_Service_DeploymentManager_Help');
