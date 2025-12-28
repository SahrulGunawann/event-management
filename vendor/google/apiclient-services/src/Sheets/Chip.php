<?php


namespace Google\Service\Sheets;

class Chip extends \Google\Model
{
  protected $personPropertiesType = PersonProperties::class;
  protected $personPropertiesDataType = '';
  protected $richLinkPropertiesType = RichLinkProperties::class;
  protected $richLinkPropertiesDataType = '';

  
  public function setPersonProperties(PersonProperties $personProperties)
  {
    $this->personProperties = $personProperties;
  }
  
  public function getPersonProperties()
  {
    return $this->personProperties;
  }
  
  public function setRichLinkProperties(RichLinkProperties $richLinkProperties)
  {
    $this->richLinkProperties = $richLinkProperties;
  }
  
  public function getRichLinkProperties()
  {
    return $this->richLinkProperties;
  }
}


class_alias(Chip::class, 'Google_Service_Sheets_Chip');
