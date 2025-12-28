<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicEvidenceRegionalRequirements extends \Google\Collection
{
  protected $collection_key = 'regionalRequirementsEntries';
  protected $regionalRequirementsEntriesType = AdPolicyTopicEvidenceRegionalRequirementsRegionalRequirementsEntry::class;
  protected $regionalRequirementsEntriesDataType = 'array';

  
  public function setRegionalRequirementsEntries($regionalRequirementsEntries)
  {
    $this->regionalRequirementsEntries = $regionalRequirementsEntries;
  }
  
  public function getRegionalRequirementsEntries()
  {
    return $this->regionalRequirementsEntries;
  }
}


class_alias(AdPolicyTopicEvidenceRegionalRequirements::class, 'Google_Service_DisplayVideo_AdPolicyTopicEvidenceRegionalRequirements');
