//const isSupported = () => typeof window !== 'undefined';

export const getWindowWidth = () => {
	//if (!isSupported()) {
	//	return 0;
	//}

	return (
		window.innerWidth && document.documentElement.clientWidth
			? Math.min(window.innerWidth, document.documentElement.clientWidth)
			: window.innerWidth ||
			document.documentElement.clientWidth ||
			document.getElementsByTagName('body')[0].clientWidth
	)
}

export default getWindowWidth