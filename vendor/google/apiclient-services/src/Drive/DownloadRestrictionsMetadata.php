<?php


namespace Google\Service\Drive;

class DownloadRestrictionsMetadata extends \Google\Model
{
  protected $effectiveDownloadRestrictionWithContextType = DownloadRestriction::class;
  protected $effectiveDownloadRestrictionWithContextDataType = '';
  protected $itemDownloadRestrictionType = DownloadRestriction::class;
  protected $itemDownloadRestrictionDataType = '';

  
  public function setEffectiveDownloadRestrictionWithContext(DownloadRestriction $effectiveDownloadRestrictionWithContext)
  {
    $this->effectiveDownloadRestrictionWithContext = $effectiveDownloadRestrictionWithContext;
  }
  
  public function getEffectiveDownloadRestrictionWithContext()
  {
    return $this->effectiveDownloadRestrictionWithContext;
  }
  
  public function setItemDownloadRestriction(DownloadRestriction $itemDownloadRestriction)
  {
    $this->itemDownloadRestriction = $itemDownloadRestriction;
  }
  
  public function getItemDownloadRestriction()
  {
    return $this->itemDownloadRestriction;
  }
}


class_alias(DownloadRestrictionsMetadata::class, 'Google_Service_Drive_DownloadRestrictionsMetadata');
