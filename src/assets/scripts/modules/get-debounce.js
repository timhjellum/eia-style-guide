//const isSupported = () => typeof window !== 'undefined';

export const getDebounce = (func, time) => {
	//if (!isSupported()) {
	//	return 0;
	//}



			var time = time || 100 // 100 by default if no param
			var timer
			return function (event) {
				if (timer) clearTimeout(timer)
				timer = setTimeout(func, time, event)
			}


}

export default getDebounce