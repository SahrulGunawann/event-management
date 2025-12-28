<?php


namespace Google\Service\SQLAdmin;

class SqlInstancesRescheduleMaintenanceRequestBody extends \Google\Model
{
  protected $rescheduleType = Reschedule::class;
  protected $rescheduleDataType = '';

  
  public function setReschedule(Reschedule $reschedule)
  {
    $this->reschedule = $reschedule;
  }
  
  public function getReschedule()
  {
    return $this->reschedule;
  }
}


class_alias(SqlInstancesRescheduleMaintenanceRequestBody::class, 'Google_Service_SQLAdmin_SqlInstancesRescheduleMaintenanceRequestBody');
