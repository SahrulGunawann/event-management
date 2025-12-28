<?php


namespace Google\Service\AbusiveExperienceReport;

class ViolatingSitesResponse extends \Google\Collection
{
  protected $collection_key = 'violatingSites';
  protected $violatingSitesType = SiteSummaryResponse::class;
  protected $violatingSitesDataType = 'array';

  
  public function setViolatingSites($violatingSites)
  {
    $this->violatingSites = $violatingSites;
  }
  
  public function getViolatingSites()
  {
    return $this->violatingSites;
  }
}


class_alias(ViolatingSitesResponse::class, 'Google_Service_AbusiveExperienceReport_ViolatingSitesResponse');
