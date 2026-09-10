<?php

Schedule::command('signatures:clear')->daily()->at('00:30');
Schedule::command('reports:prune')->hourly();
Schedule::command('backup:clean')->daily()->at('01:30');
Schedule::command('backup:run')->daily()->at('02:30');
Schedule::command('sandbox:purge')->daily()->at('03:30');
