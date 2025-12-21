<?php


namespace Google\Service\Compute;

class InstanceTemplatesScopedList extends \Google\Collection
{
  protected $collection_key = 'instanceTemplates';
  protected $instanceTemplatesType = InstanceTemplate::class;
  protected $instanceTemplatesDataType = 'array';
  protected $warningType = InstanceTemplatesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setInstanceTemplates($instanceTemplates)
  {
    $this->instanceTemplates = $instanceTemplates;
  }
  
  public function getInstanceTemplates()
  {
    return $this->instanceTemplates;
  }
  
  public function setWarning(InstanceTemplatesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(InstanceTemplatesScopedList::class, 'Google_Service_Compute_InstanceTemplatesScopedList');
