<?php


namespace Google\Service\Vault;

class ReopenMatterResponse extends \Google\Model
{
  protected $matterType = Matter::class;
  protected $matterDataType = '';

  
  public function setMatter(Matter $matter)
  {
    $this->matter = $matter;
  }
  
  public function getMatter()
  {
    return $this->matter;
  }
}


class_alias(ReopenMatterResponse::class, 'Google_Service_Vault_ReopenMatterResponse');
