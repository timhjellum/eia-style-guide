const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin")
const TerserPlugin = require("terser-webpack-plugin")
//const BundleAnalyzerPlugin = require('webpack-bundle-analyzer').BundleAnalyzerPlugin;
//const OptimizeCssAssetsPlugin = require("optimize-css-assets-webpack-plugin")

const path = require('path')

module.exports = {
	mode: 'production',
	devtool: 'source-map',
	entry: './src/build-scripts/imports-ieo.js',
	output: {
		path: path.resolve(__dirname, '../../'),
		filename: 'scripts/global.ieo.min.js',
	},
	stats: {
		colors: true,
		modules: true,
		reasons: true,
		errorDetails: true
	  },

	module: {
		rules: [{
			test: /\.js$/,
			exclude: /(node_modules)/,
			use: {
				loader: 'babel-loader',
				options: {
					presets: ['@babel/preset-env']
				}
			}
		},
		{
			test: /\.(css)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader', 'less-loader']
		},
		{
			test: /\.(less)$/,
			use: [MiniCssExtractPlugin.loader, 'css-loader']
		}
		]
	},

	optimization: {
		//minimize: true,
		minimizer: [
			new TerserPlugin({
				terserOptions: {
					parse: {
						ecma: 8
					},
					compress: {
						ecma: 5,
						warnings: false,
						comparisons: false,
						inline: 2
					},
					output: {
						ecma: 5,
						comments: false,
						ascii_only: true
					}
				},
				//sourceMap: shouldUseSourceMap
			}),
			new CssMinimizerPlugin()
		],
	},

	plugins: [
		new MiniCssExtractPlugin({ filename: 'styles/global.ieo.min.css' }),
		//new BundleAnalyzerPlugin({
		//	generateStatsFile: true
		//})
	],
	externals: {
		jquery: "jQuery",
		jqueryui: "jqueryui"
	},
}
