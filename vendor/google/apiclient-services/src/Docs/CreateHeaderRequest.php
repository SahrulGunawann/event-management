<?php


namespace Google\Service\Docs;

class CreateHeaderRequest extends \Google\Model
{
  
  public const TYPE_HEADER_FOOTER_TYPE_UNSPECIFIED = 'HEADER_FOOTER_TYPE_UNSPECIFIED';
  
  public const TYPE_DEFAULT = 'DEFAULT';
  protected $sectionBreakLocationType = Location::class;
  protected $sectionBreakLocationDataType = '';
  
  public $type;

  
  public function setSectionBreakLocation(Location $sectionBreakLocation)
  {
    $this->sectionBreakLocation = $sectionBreakLocation;
  }
  
  public function getSectionBreakLocation()
  {
    return $this->sectionBreakLocation;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(CreateHeaderRequest::class, 'Google_Service_Docs_CreateHeaderRequest');
