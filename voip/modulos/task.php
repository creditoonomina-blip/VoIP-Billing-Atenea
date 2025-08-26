<?php 

	$this->Vista("task");

	if($this->logeado())
	{


		$this->memoria = "Ningun dato de memoria";
		$this->cpu = "Ningun dato de cpu";

		function getServerMemoryUsage()
		{
			$free = shell_exec('free');
			$free = (string)trim($free);
			$free_arr = explode("\n", $free);
			$mem = explode(" ", $free_arr[1]);
			$mem = array_filter($mem);
			$mem = array_merge($mem);
			$memory_usage = $mem[2]/$mem[1]*100;

			return $memory_usage;
		}

		function getServerCpuUsage()
		{
			$load = sys_getloadavg();
			return $load[0];

		}

		$this->memoria = getServerMemoryUsage();
		$this->cpu  = getServerCpuUsage();

	}
?>